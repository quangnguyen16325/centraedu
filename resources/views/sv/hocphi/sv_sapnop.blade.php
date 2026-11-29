@extends('sv.sv_master')
@section('content')

    <!-- page content -->
<?php

	
	
		$hoadon = DB::select("SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?", [$nhHienhanh->id, $ttSv->nganh_id, $ttSv->khoahoc_id]);
		
		if ($hoadon == null) die("Vui lòng liên lạc Phòng Kế hoạch Tài chính (02363667114) để xem đơn giá học phí của bạn");
		$hoadon = $hoadon[0];
		
		
			
?>
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
				
					  
<br/>
<br/>

<?php

        
			
		 $hocphi  = \App\Entity\SVlophocphan::select('*')
				//->join("table_hocphi",function($join){
					//	$join->on("table_hocphi.hocphan_id","=","table_svlophocphan.hocphan_id")
						//	 ->on("table_hocphi.masv","=","table_svlophocphan.masv")
							// ->on("table_hocphi.namhoc","=","table_svlophocphan.namhoc")
							 //->on("table_hocphi.hocky","=","table_svlophocphan.hocky");
					//})
				->join('table_hocphan','table_svlophocphan.hocphan_id','table_hocphan.id')
				->join('table_lophocphan','table_svlophocphan.idlop','table_lophocphan.id')
				->join('table_sinhvien','table_sinhvien.masv','table_svlophocphan.masv')
				//->join('table_hocphi','table_hocphi.masv','table_hocphi.masv')
				->where('table_svlophocphan.masv',$ttSv->masv)
				->where('table_svlophocphan.namhoc',$nhHienhanh->id)
				->where('table_svlophocphan.hocky',$nhHienhanh->hocky)
				->where('table_svlophocphan.trangthai', '<>', 2)
				->whereNull('table_lophocphan.lhp_id')
				->orderBy('table_svlophocphan.lanhoc')
				->orderBy('table_lophocphan.tenlop')
				->select('*', 'table_svlophocphan.trangthai AS tt', 'table_lophocphan.id AS lid', 'table_svlophocphan.id AS svid')
				->get();
				
		
				
						

?>
<div class="x_title">
                    <h2>Hình thức nộp học phí theo thông báo chính thức của Phòng Kế hoạch Tài Chính</h2>
                    <div class="clearfix"></div>
                  </div>
				
                  <div class="x_content">
				  
					  
</div>


<table class="table table-striped jambo_table bulk_action">
                <thead>
                    <tr class="headings">
                        
                        <th class="column-title">STT</th>
                        <th class="column-title">Lớp học phần</th>
                        
                        <th class="column-title">Lần học</th>
                         <th class="column-title">Số tín chỉ</th>
                        <th width="1%" class="column-title"><div style="text-align:right">Tiền học</div></th>
                        <td ><div style="text-align:center">Hóa đơn</div></td>
                        <th class="bulk-actions" colspan="7">
                            <a class="antoo" style="color:#fff; font-weight:500;">Đã chọn ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                        </th>
                    </tr>
                </thead>
                <tbody>
				<?php
				$array_co = array();
				$problem = false;
				$tien = 0;
				$tien2 = 0;
				$tongtong = 0;
				$tongtc= 0;
				?>
                  @if($hocphi == NULL || $hocphi=="")
                    <tr><td colspan="10">Chưa có hóa đơn</td></tr>
                  @else
                    @foreach ($hocphi as $key=>$hp)
				
				<?php
				if ($hp->trangthai == 2) continue;
				$tien += $hp->lanhoc==1 ? $hoadon->dongia_hocmoi*$hp->soTC  : $hoadon->dongia_hoclai*$hp->soTC;
				$tien2 += $hp->lanhoc==1 ? $hoadon->dongia_hocmoi*$hp->soTC  * 0.95 : $hoadon->dongia_hoclai*$hp->soTC * 0.95;
				if (!in_array($hp->hocphan_id, $array_co)){
					$array_co[] = $hp->hocphan_id;
				}else{
					$problem = true;
				}
				$tongtc +=$hp->soTC;
				?>
				 <?php
					  if ($hp->lanhoc == "2") {
						  echo "<tr style='background: #337ab7;color: #FFF;'>"; 
					  }else {
						  echo "<tr class='even pointer'>";
					  }
					  ?>
                          
                        
                       
					   <td class=" " align="center">{!! $key+1 !!}</td>
                        <td title="{!!$hp->lid!!}">{!!$hp->tenlop!!}</td>
                        
                        <td>{!!$hp->lanhoc!!}</td>
                        <td id="stc{!!$hp->hpid!!}">{{$hp->soTC}}</td>
						<td align="right" id="hp{!!$hp->hpid!!}" value="78">{!! number_format(($hp->lanhoc==1)?$hoadon->dongia_hocmoi*$hp->soTC:$hoadon->dongia_hoclai*$hp->soTC) !!}</td>
                         <td align="center">
						 
						 <?php 
						 
						 $tongtong += $hp->lanhoc==1 ? $hoadon->dongia_hocmoi*$hp->soTC : $hoadon->dongia_hoclai*$hp->soTC;
						  if ($hp->dathu) {
							  $time = strtotime($hp->ngaythu);
								
							echo  $hp->sobienlai." thu ngày <i>".date('d/m/Y',$time)."</i> &nbsp; &nbsp;";
						  }else {
						  echo "";}?>
						  
                            @if(($hp->dathu))
                            <?php 
                            $str = "[";
                                foreach ($hocphi as $h) {
                                    if($h->sobienlai==$hp->sobienlai){
                                        $str=$str.'"'.$h->hpid.'",';
                                    }

                                }
                                 $str=substr($str, 0,strlen($str)-1)."]";
                             ?> 
                            
                            @endif
							
						  
							  <?php if ($hp->lanhoc == 1) echo "Học mới"; else echo "<b style='color: #FFF'>PHÒNG ĐÀO TẠO ĐÃ DUYỆT</b>";?>
							  <?php
							  if (session()->get('emailadmin') && session()->get('emailctsv') == ""){
								  ?>
							  
							 <a onclick="return confirm('Bạn có chắc chắn đổi lớp học phần này không? Đây là một thao tác rất nguy hiểm bạn cần cân nhắc trước khi thực hiện')" href="/admincp/chuyen-sinh-vien-lhp/<?php echo $hp->svid;?>"><button type="button" class="btn btn-warning">Đổi lớp</button>  </a>
							 <?php if($hp->tt != 0) {?>
							 <a onclick="return confirm('Bạn có chắc chắn xóa SV ra khỏi lớp học phần này không? Đây là một thao tác rất nguy hiểm bạn cần cân nhắc trước khi thực hiện')" href="/admincp/xoa-lop-hoc-phan?id=<?php echo $hp->svid;?>"><button type="button" class="btn btn-warning">Xóa LHP</button>  </a>
							 <?php }
							  }
							 ?>
							 
							  
                         </td>
                    </tr>
                    @endforeach
                  @endif
				  <tr>
					<td></td>
					<td>Tổng</td>
					<td></td>
					<td><?php echo $tongtc;?></td>
					<td align="right"><b><?php echo number_format($tongtong);?></b></td>
					<td></td>
				  </tr>
				  <?php				  
				  //TRUONG HOP CO GIAM HOC PHI
					$giam = DB::select("SELECT * FROM table_hocphi_giam WHERE hocky=".$nhHienhanh->hocky." AND namhoc=".$nhHienhanh->id." AND masv LIKE '".$ttSv->masv."'");

					if (count($giam) > 0){
					?>
				  <tr>
					<td></td>
					<td>Giảm <?php echo $giam[0]->ghichu;?></td>
					<td></td>
					<td></td>
					<td align="right"><b><?php echo number_format($giam[0]->tiengiam);?></b></td>
					<td></td>
				  </tr>
				  
				  <tr>
					<td></td>
					<td><b>Số tiền thực nộp</b></td>
					<td></td>
					<td></td>
					<td align="right"><b style="color: red"><?php echo number_format($tien - $giam[0]->tiengiam);?></b></td>
					<td></td>
				  </tr>
				  <?php } ?>
                </tbody>
            </table>
            <?php
			if (!$problem){
			?>
			
			<h4> Tổng TC: <span style="color: red" id="sotc"><?php echo $tongtc;?></span> TC (Đơn giá: <?php echo number_format($hoadon->dongia_hocmoi);?>đ / TC)</h4>
            
			<?php
			}else {//if ($xacnhan != "HP"){
			?>
			<div class="alert alert-danger"><strong>Cảnh báo</strong>
            <br/>Khối lượng đăng ký của bạn trong học kỳ này <span style="color: #FFF" id="sotc">gặp vấn đề</span>. Vui lòng <a style="color: yellow" href="https://fb.com/daotao.vku.udn.vn">inbox Fanpage Phòng Đào tạo</a> hoặc liên lạc 02363667113 để được hỗ trợ trước khi nộp học phí
			</div>
			
			
		
		
			<?php } ?>
			
			
			<div class="x_title">
                    <h2>Danh sách học phí và các khoản phí đã nộp học kỳ này</h2>
                    <div class="clearfix"></div>
                  </div>
				  
			
    <table class="table table-bordered table-inverse table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <td>Số biên lai</td>
                <td>Biên lai</td>
                <td>Người thu</td>
                <td>Ngày thu</td>
            </tr>
        </thead>
        <tbody>
            <tr>
      @if($hoadonlist == NULL || count($hoadonlist)==0)
            <tr><td colspan="5">
		<button type="submit" class="btn btn-danger" disabled="">Bạn chưa nộp học phí</button>  
		</td></tr>
            @else
				
			<?php
			$hoadons = array();
			?>
        @foreach ($hoadonlist as $key=>$item)
	<?php
		if (!in_array($item->sobienlai, $hoadons)){
			$hoadons[] = $item->sobienlai;
		}else{
			continue;
		}
	?>
          @if($item->sobienlai)
            <td> {{$key+1}} </td>
             <td> 
			 <a href="/admincp/hoc-phi/xuathoadon?hocky=<?php echo isset ($_GET['hocky']) ? $_GET['hocky'] : "2";?>&namhoc=<?php echo isset($_GET['namhoc']) ? $_GET['namhoc'] : 4;?>&maSV=<?php echo Request::get('masv');?>&sobienlai=<?php echo $item->sobienlai;?>">
			 {{sprintf('%0' . 7 . 's', $item->sobienlai )}} 
			 </a>
			 </td>
             <?php 
             $tongtien = 0;
                                $str = "[";
								
								
                                    foreach ($hocphi as $h) {
										
                                        if($h->sobienlai == $item->sobienlai){
											
                                            $str=$str.'"'.$h->hpid.'",';
                                            $tongtien+= ($h->lanhoc==1)?$hoadon->dongia_hocmoi*$h->soTC:$hoadon->dongia_hoclai*$h->soTC;
											
                                        }
                                    }
                                     $str=substr($str, 0,strlen($str)-1)."]";
                                 ?> 
								 <?php 
								 $tongtien = 0;

								 if ($item->khoanthu_id != "") {
									 $khoankhac = DB::select("SELECT a.*, b.tenkhoanthu, b.mauso, b.kihieu FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND b.hocky=".Request::get('hocky')." AND b.namhoc=".Request::get('namhoc')." AND a.masv LIKE '".Request::get('masv')."' AND a.khoanthu_id = ".$item->khoanthu_id);
									 
									if (count($khoankhac) > 0) {
										$tongtien = $khoankhac[0]->sotien;
									}
								 }
			 
                                $str = "[";
                                    foreach ($hocphi as $h) {
										
                                        if($h->sobienlai == $item->sobienlai){
											
                                            $str=$str.'"'.$h->hpid.'",';
                                            $tongtien+= ($h->lanhoc==1)?$hoadon->dongia_hocmoi*$h->soTC:$hoadon->dongia_hoclai*$h->soTC;
                                        }
                                    }
                                     $str=substr($str, 0,strlen($str)-1)."]";
                                 ?> 
                                 <td> <a href="/sv/xuathoadon?namhoc=<?php echo $item->namhoc;?>&hocky=<?php echo $item->hocky;?><?php 
								if (strpos($item->sobienlai, 'HP') !== false) {
								}else{
									echo "&sobienlai=".$item->sobienlai;
								}
								?>"><i class="fa fa-print"></i></a>
								 </td>
                             
                                     <td>{{$item->hodem." ".$item->ten }}</td>
                                 <td>
 
								 <?php
								 $time = strtotime($item->ngaythu);
								echo date('d/m/Y',$time);  
								 ?>
								 </td>
								

                                 </tr>
        @endif
        @endforeach
      @endif
        </tbody>
    </table>
			
			
			
                      </div>
					  Lưu ý: <br/>
					  - Các khoản phí tạm phí của Tân sinh viên K21 sẽ sớm được cập nhật.<br/>
					  - Mọi vấn đề phát sinh liên quan tới học Học phí và các khoản phí, sinh viên liên lạc trực tiếp qua số điện thoại: <i>02363667114</i>
                      <div class="clearfix"></div>
                    </div>        
                        
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


    <!-- /page content -->
@stop