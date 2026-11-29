@extends('phuhuynh.sv_master')
@section('content')

    <!-- page content -->
<?php


use App\Entity\Nganh;

			
			$hocphi = DB::select("select a.*, b.* FROM table_hocphi AS a, table_hocphan AS b where a.hocphan_id =b.id AND a.masv = ?", [$ttSv->masv]);
			
?>
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
				
          
			
			<div class="x_title">
                    <h2>Danh sách học phí đã nộp (cập nhật từ 12/2019)</h2>
                    <div class="clearfix"></div>
                  </div>
				  
			
    <table class="table table-striped jambo_table bulk_action">
        <thead>
            <tr>
                <th>STT</th>
                <td>Số biên lai</td>
                <td align="right">Số tiền</td>
                <td>Người thu</td>
                <td>Ngày thu</td>
                <td>Biên lai</td>
                <td>Chi tiết</td>
            </tr>
        </thead>
        <tbody>
            <tr>
			<?php
			$tongtong = 0;
      if($hoadonlist == NULL || count($hoadonlist)==0){
		  ?>
            <tr><td colspan="6">
		<button type="submit" class="btn btn-danger" disabled="">Bạn chưa nộp học phí</button>  
		</td></tr>
            	
			<?php
	  }else{
			
			$hoadons = array();
		
		foreach ($hoadonlist as $key=>$item){
			
			$hoadon = DB::select("SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?", [$item->namhoc, $ttSv->nganh_id, $ttSv->khoahoc_id]);
			
			if ($hoadon == null) continue;
			$hoadon = $hoadon[0];
			
			
			
		
			if (!in_array($item->sobienlai, $hoadons)){
				$hoadons[] = $item->sobienlai;
			}else{
				continue;
			}
	
          if($item->sobienlai){
			  ?>
            <td> <?php echo $key+1;?> </td>
             <td> <?php echo sprintf('%0' . 7 . 's', $item->sobienlai );?> </td>
             <?php 
             $tongtien = 0;
                                $str = "[";
								
								
                                    foreach ($hocphi as $h) {
										
                                        if($h->sobienlai == $item->sobienlai){
											$str=$str.'"'.$h->hocphan_id.'",';
                                            $tongtien+= ($h->lanhoc==1)?$hoadon->dongia_hocmoi*$h->soTC:$hoadon->dongia_hoclai*$h->soTC;
                                        }
                                    }
                                     $str=substr($str, 0,strlen($str)-1)."]";
                                 ?> 
								 <?php 
             $tongtien = 0;

			 if ($item->khoanthu_id != "") {
				 
				 $khoankhac = DB::select("SELECT a.*, b.tenkhoanthu, b.mauso, b.kihieu FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND b.hocky=".$item->hocky." AND b.namhoc=".$item->namhoc." AND a.masv LIKE '".$item->masv."' AND a.khoanthu_id = ".$item->khoanthu_id);
				 
				if (count($khoankhac) > 0) {
					$tongtien += $khoankhac[0]->sotien;	
				}else{
					$khoankhac = DB::select("SELECT a.*, b.tenkhoanthu, b.mauso, b.kihieu FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND a.masv LIKE '".$item->masv."' AND a.sobienlai = ? ", [$item->sobienlai]);
					$tongtien += $khoankhac[0]->sotien;	
				}

			 }
			 
                                $str = "[";
                                    foreach ($hocphi as $h) {
										
										
										
										
                                        if($h->sobienlai == $item->sobienlai){
											
											
                                            $str=$str.'"'.$h->hocphan_id.'",';
                                            $tongtien+= ($h->lanhoc==1)?$hoadon->dongia_hocmoi*$h->soTC:$hoadon->dongia_hoclai*$h->soTC;
										//	echo $h->sobienlai. " ".$item->sobienlai. "=";
											//echo $tongtien."<br/>";
                                        }
                                    }
                                     $str=substr($str, 0,strlen($str)-1)."]";
                                 ?> 
                                 <td align="right"><?php 
								 $tongtong+=$tongtien;
								 echo number_format($tongtien);?>
								 
								 
								 <?php
								 if ($item->khoanthu_id == ""){
								 $giam = DB::select("SELECT * FROM table_hocphi_giam WHERE hocky=".$item->hocky." AND namhoc=".$item->namhoc." AND masv LIKE '".$item->masv."'");
								 if (count($giam)>0){
									 echo "<br/>- ".number_format($giam[0]->tiengiam)." <i>(Giảm ".$giam[0]->ghichu.")</i>";
									 echo "<br/>".number_format($tongtien-$giam[0]->tiengiam);
									 $tongtong -=$giam[0]->tiengiam;
								 }
								 }
								 ?>
								 </td>
                             
                                     <td><?php echo $item->hodem." ".$item->ten ;?></td>
                                 <td>
 
								 <?php
								 $time = strtotime($item->ngaythu);
								echo date('d/m/Y',$time);  
								 ?>
								 </td>
								 <td>
                                
								<?php echo $item->sobienlai;?>
                                </td>
								<td> <a href="/sv/xuathoadon?namhoc=<?php echo $item->namhoc;?>&hocky=<?php echo $item->hocky;?><?php 
								if (strpos($item->sobienlai, 'HP') !== false) {
								}else{
									echo "&sobienlai=".$item->sobienlai;
								}
								?>"><i class="fa fa-print"></i></a></td>

                                 </tr>
        
        <?php
		}
		}
	  }
		?>
			<tr>
				<td colspan="2">Tổng</td>
				<td colspan="1" align="right"><b>
				<?php 
								 
								 echo number_format($tongtong);?></b>
				</td>
				<td colspan="4"></td>
			</tr>
        </tbody>
    </table>
			
			
			<div class="x_title">
                    <h2>Danh sách học phí được hoàn trả (cập nhật từ 12/2019)</h2>
                    <div class="clearfix"></div>
                  </div>
				  
			<?php
			$hocphi_giam = DB::select("select a.*, b.* FROM table_hocphi_giam AS a, table_namhoc_hocky AS b where a.namhoc = b.id  AND a.hocky = b.hocky AND a.masv = ?", [$ttSv->masv]);
			?>
                         <table class="table table-striped jambo_table bulk_action">
        <thead>
            <tr>
                <th>STT</th>
                <td>Số tiền hoàn trả</td>
                <td>Thời gian học</td>
                <td>Lý do</td>
            </tr>
        </thead>
        <tbody>
		<?php
		$i=0;
		foreach ($hocphi_giam as $hp){
			?>
            <tr>
				<td><?php echo++$i;?></td>
				<td>
					<?php echo number_format($hp->tiengiam);?>
				</td>
				<td>
					Học kỳ <?php echo $hp->hocky;?> - <?php echo $hp->nambatdau;?>/<?php echo $hp->namketthuc;?>
				</td>
				
				<td>
					<?php echo ($hp->ghichu);?>
				</td>
			</tr>
			<?php
		}
		?>
			</tbody>
		</table>
                      </div>
                      <div class="clearfix"></div>
					  
					  Lưu ý: Các khoản phí tạm phí của Tân sinh viên sẽ sớm được cập nhật
					  
                    </div>        
                        
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


    <!-- /page content -->
@stop