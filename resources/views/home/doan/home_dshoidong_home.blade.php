@section('pageTitle', 'Danh sách hội đồng bảo vệ đồ án')
@include('home.common.header') 

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Các hội đồng
          <small>

            <select class="hocky">
              <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
              ?>
              @if ($nhHienhanh["hocky"]==1)
              @php
                  $hk1 = "selected";
              @endphp
              @elseif ($nhHienhanh["hocky"]==2)
              @php
                  $hk2 = "selected";
              @endphp

              @elseif ($nhHienhanh["hocky"]==3)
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
				if (!in_array($item['id'], $array)) $array[] = $item['id'];
					else continue;
                $namhientai = "";
                ?>
                @if ($nhHienhanh["id"]==$item['id'])
                @php
                    $namhientai = "selected";
                @endphp
                @else
                  $namhientai = "";
                @endif
                <option {{$namhientai}} value="{!! $item['id'] !!}">
                  Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
                </option>
              @endforeach
            </select>
          </small>
		  </h2>
		  
		 <div style="float:right">
			<a href="<?php echo route("ad.getThemHoiDong");?>?id=<?php echo $id;?>">
			<button class="btn btn-success">
				Thêm
			</button>
			</a>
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
            <th>Tên hội đồng</th>
			<th>Phòng</th>
			<th>Số lượng</th>
            <th>Ngày bắt đầu</th>
            <th>Giờ</th>
            <th>Thành viên hội đồng 1</th>
            <th>Thành viên hội đồng 2</th>
            <th>Thành viên hội đồng 3</th>
            <th>Thao tác</th>
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
			$tong = 0;
			
			foreach($danhsachchitiet as $s){
				
			
			
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php echo $stt;?>
				</td>
                <td>
					<?php echo $s->ten;?> <br/>
					<?php
					$select = DB::select("SELECT * FROM table_doan  WHERE hoidong_id = ? ", [$s->idhoidong]);
						echo count($select)." sinh viên";
					
					?>
				</td>
				<td width="">
				
				<b><?php echo $s->tenphong;?></b>
				(Khu <?php echo $s->tenkhu;?>) - <?php echo $s->loaiphong;?></br>
				<a target="_blank" href="<?php echo $s->phongonline;?>">Link phòng online</a>
				</td>
				
				<td width="">
					<?php
					$sl = DB::select("SELECT COUNT(doan_chitiet_id) AS sl FROM table_doan WHERE hoidong_id = ".$s->idhoidong);
					echo $sl[0]->sl;
					$tong+=$sl[0]->sl;
			
			
			?>
				
				</td>
				<td width="">
				
				<?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?>
				</td>
				
				<td width="">
				
				<?php echo $s->giovaosang;?>
				</td>
					
				
				<td width="">
				<?php echo $s->tenthanhvien1;?>
				
				</td>
				
			<td width="">
				<?php echo $s->tenthanhvien2;?>
				
				</td>
				<td width="">
				<?php 
				if ($s->thanhvien3 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien3]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten);
					
				}
				
				?>
				
				</td>
                <td>
				
				<a href="/admincp/hoi-dong/in-danh-sach-hoi-dong/<?php echo $s->idhoidong;?>"><button class="btn btn-primary">Xem danh sách</button></a>
				<a target="_blank" href="/danh-sach-hoi-dong/<?php echo $s->idhoidong;?>"><button class="btn btn-warning">Danh sách web</button></a>
				<a href="/admincp/hoi-dong/in-danh-sach-hoi-dong2/<?php echo $s->idhoidong;?>"><button class="btn btn-primary">In chi tiết</button></a>
				<a href="/admincp/hoi-dong/in-danh-sach-hoi-dong3/<?php echo $s->idhoidong;?>"><button class="btn btn-primary">In danh sách thi</button></a>
				<br/>
				<a href="/admincp/hoi-dong/nhap-diem/<?php echo $s->idhoidong;?>"><button class="btn btn-success">Nhập điểm hội đồng</button></a>
				<br/>
				
				</td>
			
              </tr>
            <?php

			}
			?>
          </tbody>
        </table>
		
		Danh sách dư án được bảo vệ là: <?php echo $tong;?>
		
      </div>
	
   
  
	 
  </div>

  <!-- /top tiles -->
<!-- /page content -->
@include('home.common.footer') 