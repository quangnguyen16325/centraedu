@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Đồ Án
          <small>

            <select class="hocky">
              <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
              ?>
              @if ($nhHienhanh['hocky']==1)
              @php
                  $hk1 = "selected";
              @endphp
              @elseif ($nhHienhanh['hocky']==2)
              @php
                  $hk2 = "selected";
              @endphp

              @elseif ($nhHienhanh['hocky']==3)
              @php
                  $hk3 = "selected";
              @endphp
              @endif

                 <option {{$hk1}} value="1">Học kỳ 1</option>
                  <option  {{$hk2}} value="2">Học kỳ 2</option>
                  <option  {{$hk3}} value="3">Học kỳ hè</option>
            </select>
            <!-- Năm học -->
            <select class="namhoc">
			<?php
				$array = array();
			?>
              @foreach ($namhoc as $item)
                <?php
				if (!in_array($item->id, $array)) $array[] = $item->id;
					else continue;
                $namhientai = "";
                ?>
                @if ($nhHienhanh['id']==$item->id)
                @php
                    $namhientai = "selected";
                @endphp
                @else
                  $namhientai = "";
                @endif
                <option {{$namhientai}} value="{!! $item->id !!}">
                  Năm học {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
                </option>
              @endforeach
            </select>
          </small>
		  </h2>
		  <script>
		  $( document ).ready(function() {
			$('#doan').on('change', function() {
			  if ( this.value != 0){
				  $(location).attr("href", "/admincp/danh-sach-khong-cho-bao-ve/"+this.value);
			  }else{
				  $(location).attr("href", "/admincp/danh-sach-khong-cho-bao-ve");
			  }
			});
		});
		  
		  </script>
		  
		  
		  <!-- Năm học -->
            <div style="float:right">
			 
			<select class="form-control" id="doan">
				
				<option value="0">Tất cả đồ án cơ sở/ đề án</option>
				<?php
				$array_name = array();
				
				$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
				
				
				$doan_value2 = DB::select("SELECT id, tenhocphan FROM table_hocphan WHERE id IN(".$doan->values.")  ORDER BY tenhocphan");
		
				foreach ($doan_value2 as $da){
					?>
					<option <?php echo $id == $da->id ? "selected" : "";?> value="<?php echo $da->id;?>"><?php echo $da->tenhocphan;?></option>
					<?php
				}
				?>
				
            </select>
			</div>
        
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Lớp học phần</th>
			<th>Giảng viên</th>
            <th>Đồ án không đạt yêu cầu</th>
            <th>Thao tác</th>
			</tr>
          </thead>

		  <?php 
		  $total_sosvhd = 0;
		  $total_sodexuat = 0;
		  $total_soduocuyet = 0;
		  $total_sobaocao = 0;
		  $total_socam = 0;
		 ?>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dsLophp as $item)
			
			<?php 
		 
			$sosvhd = 0;
			$sodexuat = 0;
			$soduocuyet = 0;
			$sobaocao = 0;
			$socam = 0;
	
			$soduocduyet = 0;
			$sodetai = 0;
			$sodanopbaocao = 0;
			$chophepbaove = 0;
			
			$danhsachchitiet = DB::select("SELECT a.*, b.*, c.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c WHERE b.masv = c.masv AND a.sv_lophocphan_id = b.id AND b.idlop =?", [$item->id]);
			$sosvhd = count($danhsachchitiet);
			
			foreach($danhsachchitiet as $s){
				if ($s->nhom != ""){
					$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
					
					if (count($nhom) > 0) {
					
						$s->tendetai = $nhom[0]->tendetai."_";
						$s->dinhhuong = $nhom[0]->dinhhuong;
						$s->ketquadukien = $nhom[0]->ketquadukien;
						$s->filedecuong = $nhom[0]->filedecuong;
						$s->filebaocao = $nhom[0]->filebaocao;
						$s->xacnhandecuong = $nhom[0]->xacnhandecuong;
					}
					
					
				}
				
				if ($s->tendetai != "") $sodetai++;
				if ($s->xacnhandecuong != "") $soduocduyet++;
				if ($s->filebaocao != "") $sodanopbaocao++;
				if ($s->chophepbaove == "1") $chophepbaove++;
			}
			$socam = $chophepbaove;
			
		?>
		
		<?php
		
			
			$total_sosvhd +=count($danhsachchitiet);
			$total_sodexuat +=$sodetai;
			$total_soduocuyet +=$soduocduyet;
			$total_sobaocao +=$sodanopbaocao;
			
			
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php
						if($item->lhp_id == ""){
							echo $stt." ";
							$stt++;							

						}
					?>
				</td>
                <td class=" ">{!! $item->tenlop !!}
				<a href="<?php echo route('ad.getDSEmail',$item->id); ?>" style='color: #FFF'>_</a>
				</td>
				<td width="">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
				
				
                <td class=" ">
					<?php
					$lydo = "";
						$i = 0;
					foreach($danhsachchitiet as $s){
						if ($s->nhom != ""){
							$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
							
							if (count($nhom) > 0) {
							
								$s->tendetai = $nhom[0]->tendetai."_";
								$s->dinhhuong = $nhom[0]->dinhhuong;
								$s->ketquadukien = $nhom[0]->ketquadukien;
								$s->filedecuong = $nhom[0]->filedecuong;
								$s->filebaocao = $nhom[0]->filebaocao;
								$s->xacnhandecuong = $nhom[0]->xacnhandecuong;
							}
							
							
						}
						
						$show = false;
						
						// DUOC XAC NHAN KHONG CHO BA VE
						if ($s->tendetai == "") {
							$show = true;
							$lydo = "Sinh viên không đăng ký đề tài với GVHD";
						}else if ($s->filedecuong == "") {
							$show = true;
							$time = strtotime($item->thoigianxacnhan);
							$lydo = "Sinh viên không nộp đề cương (".date('d-m-Y',$time).")";
						}else if ($s->chophepbaove == "1") {
							$show = true;
							$lydo = "Giảng viên hướng dẫn không đồng ý cho bảo vệ";
						}
						else{
							//NEU CHUA NOP BAI BAO CAO
							if ($s->filebaocao == ""){
								$show = true;
								$time = strtotime($item->thoigiannop);
								$lydo = "Sinh viên chưa nộp đồ án (".date('d-m-Y',$time).")";
							}
						}
						
						if ($show){
							$total_socam++;
							$i++;
							?>
							<div class="row">
								<div class="col-md-5"><b><?php echo $i;?></b>
							 
								<b>{!! $s->hodem !!} {!! $s->ten !!}</b> {!! $s->masv !!}
								</div>
								<div class="col-md-7"><i>Lý do: <?php echo $lydo;?></i></div>
							</div>
							<?php
						}
					}
					$socam = $chophepbaove;
					?>
				</td>
                <td>
				
				<a href="{{ route('gv.quanlySinhvienLHP', ['id' => $item->id]) }}"><button type="button" class="btn btn-info">Quản lý đò án</button></a></td>
			
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
	<div class="alert alert-success">
	  - Tổng sinh viên không được bảo vệ  <strong><?php echo $total_socam;?></strong><br/>
	  
	</div>  
  </div>

  <script type="text/javascript">

      function loadModelsSelectHocky(_hocky,_namhoc,_page)
      {
          var url = "{{ url('get_ajax_hocky_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.hocky').change(function(){
              $hocky = $(this).val();
              $namhoc = $('.namhoc').val();
              $page = 2;
              loadModelsSelectHocky($hocky,$namhoc,$page);
          });
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop