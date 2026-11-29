@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>
<style>
.table>tbody>tr>td {padding: 4px}
.table>tbody>tr:hover {background: #f1f9f2}
</style>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			
			DANH SÁCH CÁC LỚP HỌC PHẦN THAY THẾ ĐANG TÔ CHỨC TRONG HỌC KỲ CẦN KIỂM TRA
           
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table id="datatable-buttons" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th width="20%">Lớp học phần</th>
            <th width="10%">Giảng viên</th>
            <th>Thời khóa biểu</th>
			<th>Tuần học</th>
			<th width="30%" colspan="2">Tùy chọn</th>
			<th width="30%" colspan="2">Ghi chú khung chương trình học thay</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  $ten = "";$id_hocphanhientai2 = ""; 
		  ?>
            @foreach($dsLophp as $item)
			<?php
				
				
			if ($item->hocphan_id != $id_hocphanhientai2){
				if ($id_hocphanhientai2 != ""){
				?>
				<tr style="background: #337ab785">
					<td colspan="8"></td>
				</tr>
			<?php
				}
				$id_hocphanhientai2 = $item->hocphan_id;
			}
				
				
			
				
			/*	
			$c = DB::table('table_svlophocphan')
			->where('idlop',$item->id)
			//->where('trangthai',0)
			->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
			*/
			$c = null;
			?>
              <tr class="even pointer">
                <td class=" " align="center" <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?>>
					<?php
						$doan = false;
						if($item->lhp_id == ""){
							echo $stt." ";
							$stt++;
							$thuchanh = false;

						}else{
							$thuchanh = true;
						}
						
						//KIEM TRA MON DO AN THI BO QUA
						$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
						$hocphanId = explode(",", $doan->values);
						if(in_array($item->hocphan_id, $hocphanId)){
							$thuchanh = true;
							$doan = true;
						}
						
						//KIEM TRA GDTC
						$hocphanId = array(8,18,33,50);
						if(in_array($item->hocphan_id, $hocphanId)){
							$thuchanh = true;
						}
						
					?>
				</td>
				<?php
				
					$tenhientai = str_replace("_", "", $item->tenlop);
					if ($ten == "" || $tenhientai != $ten){
				?>
						<td <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?> class=" "><a href="#" <?php if($item->lhp_id == "") echo "style='font-weight:bold'" ?>>{!! $item->tenlop !!}</a>
					
						</td>
				<?php				
					}else{
					?>
						<td <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?>></td>
					<?php					
					}
					
					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;
					
				?>
                
                
				
				
                
                <td class=" " <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?>>
				
				<a href="<?php echo route('canbo.viewcanbo',$item->gv_id); ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</a>
				
				
				</td>
				
                <td class=" " <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?>>
					
					
					<?php echo $item->thu ? $item->thu. " | " : "";?>
					<?php echo $item->tiet ? $item->tiet. " | " : "";?>
					<?php echo $item->phong ? $item->phong. "" : "";?>
				</td>
				<td <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?>>
				<?php echo $item->tuan ? $item->tuan. "" : "";?>
				
				
				</td>
				
				
				
                <td colspan="2" class=" " <?php if($item->lhp_id == "") echo "style='border-top:solid 1px #000'";?>>
				
				
				
				<a href="<?php echo route('ad.themSinhvienLHP',$item->lid); ?>"><button style="cursor:pointer" class="btn btn-light">Kiểm tra Sinh viên học lần 2</button></a>
				
				<td>
					<?php
					$temp = DB::select("SELECT a.*, b.tenkhungchuongtrinh, c.* FROM table_khungchuongtrinh_hocphan AS a, table_khungchuongtrinh AS b, table_hocphan AS c WHERE a.id_khung = b.id AND a.id_hocphan = c.id AND a.id_hocphan_thaythe = ?", [$item->id_hocphan]);
					if (count($temp)>0){
					echo $temp[0]->tenkhungchuongtrinh." <br/> ".$temp[0]->tenhocphan." Số TC = (".$temp[0]->soTC."TC)<br/>Tìm SV ";
					}
					
					?>
				</td>
				
				
				</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script type="text/javascript">

    

      $(document).ready(function(){
          $('.tim').click(function(){
              var thu = $(".thu").val();
              var hocky = $(".hocky").val();
              var namhoc = $(".namhoc").val();
              var sapxep = $(".sapxep").val();
              
			  window.location.href = window.location.pathname+"?thu="+thu+"&hocky="+hocky+"&namhoc="+namhoc+"&sapxep="+sapxep;
              
          });
		 
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop