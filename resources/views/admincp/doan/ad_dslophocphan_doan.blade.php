@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="col-md-4">
                <h2>Danh sách Đồ Án</h2>
            </div>
            <div class="col-md-8" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                
                <select class="form-control" id="doan" style="width: auto; display: inline-block;">
                    
                    <option value="0">Tất cả đồ án cơ sở/ đề án</option>
                    <?php
                    foreach ($project_types as $da){
                        $count_text = $da->class_count > 0 ? " (" . $da->class_count . " lớp)" : "";
                        $style = $da->class_count > 0 ? "font-weight:bold; color:blue;" : "";
                        $icon = $da->class_count > 0 ? "📂 " : "";
                        ?>
                        <option style="<?php echo $style;?>" <?php echo $id == $da->id ? "selected" : "";?> value="<?php echo $da->id;?>"><?php echo $icon . $da->tenhocphan . $count_text;?></option>
                        <?php
                    }
                    ?>
                    
                </select>
                <div class="btn-group" role="group" aria-label="View Mode">
                    <a href="{{ url()->current() }}?view_mode=list" class="btn btn-primary" title="Chế độ Danh sách"><i class="fa fa-list"></i></a>
                    <a href="{{ url()->current() }}?view_mode=dashboard" class="btn btn-default" title="Chuyển sang chế độ Biểu đồ"><i class="fa fa-bar-chart"></i></a>
                </div>
            </div>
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
            <th>Tình trạng</th>
            <th>Giảng viên</th>
            <th>Tiếp SV</th>
            <th>Các mốc</th>
            <th>Quản lý sinh viên</th>
            <th>Điểm hướng dẫn</th>
			</tr>
          </thead>

		  <?php 
		  $total_sosvhd = 0;
		  $total_sodexuat = 0;
		  $total_soduocuyet = 0;
		  $total_sobaocao = 0;
		  $total_sobaove = 0;
		  $total_socam = 0;
		  
		  $email = array();
		 ?>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dsLophp as $item)
			
			<?php 
			
			if ($item->email == "") continue;
			if (!in_array($item->email, $email)){
				$email[] = $item->email;
			}
			
			$sosvhd = 0;
			$sodexuat = 0;
			$soduocuyet = 0;
			$sobaocao = 0;
			$socam = 0;
	
			$soduocduyet = 0;
			$sodetai = 0;
			$sodanopbaocao = 0;
			$chophepbaove = 0;
			
			$danhsachchitiet = DB::select("SELECT a.tendetai, a.dinhhuong, a.ketquadukien, a.filedecuong, a.filebaocao, a.xacnhandecuong, a.chophepbaove, a.doan_chitiet_id, a.nhom, b.masv FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND b.idlop =?", [$item->id]);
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
				if ($s->chophepbaove != "1") $chophepbaove++;
			}
				$chophepbaove = $sodanopbaocao - $chophepbaove;
				$total_sobaove+=$chophepbaove;
			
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
                <td class=" "><a style="font-size:18px" href="{{ route('ad.getSuaLopHPDoAn', ['id' => $item->id]) }}">{!! $item->tenlop !!}</a>
                	<br/>
					<a style="font-size:18px" href="{{ route('ad.getSuaLopHPDoAn', ['id' => $item->id]) }}"><button class="btn btn-light">Sửa lớp</button></a>
				<a href="<?php echo route('ad.getDSEmailPublic',$item->id); ?>" ><button class="btn btn-light">Email</button></a>
						<?php
						//KIEM TRA NEU DA KIEM DO KHOA DIEM THI XONG
						if ($item->trangthai == 1 || $item->trangthai == 2){}else{
						?>
				<a onclick="return confirm('Bạn có chắc muốn xóa không? Hành đồng hay RẤT nguy hiểm')" href="<?php echo route('ad.getXoaLopHPDoAn',$item->id); ?>" style='color: #FFF'><button class="btn btn-danger">Xóa lớp</button></a>
						<?php } ?>
				</td>
				<td>
				<ul>
					<li>Tổng số sinh viên: <b><?php echo count($danhsachchitiet);?></b></li>
					<li>Tổng số đề tài đăng ký: <b><?php echo $sodetai;?></b></li>
					<li>Tổng số đề tài được duyệt: <b><?php echo $soduocduyet;?></b></li>
					<li>Tổng số đề tài đã nộp báo cáo: <b><?php echo $sodanopbaocao;?></b></li>
					<li>Tổng số đề tài cho bảo vệ: <b><?php echo $chophepbaove;?></b></li>
				</ul>
				
				<a href='them-sinh-vien-lhp/<?php echo $item->id;?>' style='color:white'>_</a>
				</td>
                
                <td width="1%">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
                <td class=" ">{!! $item->thu !!} | {!! $item->tiet !!} | {!! $item->phong !!}</td>
                <td class=" ">
					<span style="color: #008000">- <b>Xác nhận:</b> 
					<?php 
						$time = strtotime($item->thoigianxacnhan);
						echo date('d-m-Y',$time);  
					?>
					
					</span><br/>
					<span style="color: red">- <b>Nộp báo cáo:</b> 
					<?php 
						$time = strtotime($item->thoigiannop);
						echo date('d-m-Y',$time);  
					?>
					</span>
				</td>
                
				<td class=" ">
				
				<a href="{{ route('ad.themSinhvienLHPDoAn', ['id' => $item->id]) }}"><button type="button" class="btn btn-secondary">Quản lý SV</button></a><br/>
				
				<a href="{{ route('gv.quanlySinhvienLHP', ['id' => $item->id]) }}"><button type="button" class="btn btn-warning">Quản lý đồ án</button></a>
				
				</td>
				<!--<td class=" "><a href="/admincp/them-sinh-vien-lhp-doan/<?php echo $item->id; ?>">Quản lý SV</a></td>-->
				<td class=" ">
					<?php if (session()->get('emailphutrach') == ""){ ?>
					<a href="{{ route('gv.nhapdiemdoan', ['id' => $item->id]) }}"><button type="button" class="btn btn-primary">Nhập điểm</button></a> <a href="{{ route('gv.getNhapdiem', ['id' => $item->id]) }}">_</a><br/>
					<a href="{{ route('gv.bangDiemhuongdandoan', ['id' => $item->id]) }}"><button type="button" class="btn btn-success">In bảng điểm</button></a>
					<?php } ?>
				
				</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
	<div class="alert alert-success">
	
	  - Tổng sinh viên hướng dẫn <strong><?php echo $total_sosvhd;?></strong><br/>
	  - Tổng sinh viên đã đăng ký đề tài <strong><?php echo $total_sodexuat;?></strong><br/>
	  - Tổng sinh viên được chấp thuận <strong><?php echo $total_soduocuyet;?></strong><br/>
	  - Tổng sinh viên đã nộp báo cáo <strong><?php echo $total_sobaocao;?></strong><br/>
	  
	  - Tổng sinh viên được bảo vệ <strong><?php echo $total_sobaove;?></strong><br/>
	  - Danh sách email <textarea>
	  <?php 
	  foreach($email as $e){
		echo $e.",";
	  }
	  ?>
	  </textarea>
	  
	</div>  
	
	<?php
	if ($id != ""){
	?>
			<a target="_blank" href="{{ route('ad.getDSLopHPDoAnChiTietRaw', ['id' => $id]) }}"><button type="button" class="btn btn-warning">Xuất dữ liệu tính giờ dạy</button></a>
			
	<?php
	}
	?>
  </div>



  <!-- /top tiles -->
<!-- /page content -->
@stop