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
				@if($xacnhan == false)
                  <div class="x_title">
                    <h2>Xác nhận học tập</h2>
                    <div class="clearfix"></div>
                  </div>

                  <div class="x_content">

                    <?php
					  if (session()->get('emailadmin')){
							?>
							  <a style="float:right" href="/admincp/dang-ky-tin-chi?masv=<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>"><button type="button" class="btn btn-success">Đăng ký thêm mới</button></a>
							  
							  
							  <div style="float:right;" class="btn btn-primary btn-group">
							  <button type="button" style="border:none;  padding:2px" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Xem thời khóa biểu</button>
							  
							  <ul class="dropdown-menu " role="menu">
								<li><a href="/admincp/lich-hoc-chi-tiet?masv=<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>" id="mailbutton" >Chi tiết</a></li>
								<li><a href="/admincp/lich-hoc?masv=<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>">Tóm tắt</a></li>
							  </ul>
							</div>
							
							<?php
					  }
					  ?>
					<code>Sinh viên chú ý</code>
					<ul>
					<li>Số tín chỉ đăng kí tối thiểu: 14 tín chỉ.</li>
					<li>Số tín chỉ đăng kí tối đa: 26 tín chỉ. Trong trường hợp sinh viên muốn học ghép, học cải thiện, sinh viên cần liên lạc trực tiếp với Phòng Đào tạo để xử lý.</li>
					
</ul>
                    <div class="table-responsive">
                      <table class="table table-striped jambo_table bulk_action">
                        <thead>
                          <tr class="headings">
						  <th>
                            <input type="checkbox" id="check-all" class="flat">
                        </th>
                            <th>STT</th>
                            <th width="28%">Tên lớp học phần</th>
                            <th align="center">Số TC</th>
                            <th>Giảng viên</th>
                            <th align="center" width="30%">Thời khóa biểu</th>
								  
							<th style="width:20%">Ghi chú</th>
							
                          </tr>
                        </thead>
                          <?php $stt = 1; 
						  
						  ?>
                        <tbody>
                          @foreach($tkb as $item)
						  <?php
						  if ($item->lanhoc == 2) {
							  echo "<tr style='background: #337ab7;color: #FFF;'>"; 
						  }else {
							  echo "<tr>";
						  }
						  ?>
                          
						  <td class="a-center ">
                            
                            <input type="checkbox" value="{!! $item->svid !!}" id="checkbox" class="flat" name="table_records">
                            
                        </td>
                              <td align="center">{!! $stt !!}</td>
                              <td align="left">{!! $item->tenlop !!}</td>
							  <td id="stc{!!$item->svid!!}">{!!$item->sotc!!}</td>
                              <span style="display:none" id="hp{!!$item->svid!!}" value="78">{!! number_format($hoadon->dongia_hocmoi*$item->sotc) !!}</span>
                              <td align="left" width="30%">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                              <td align="left">
								
								{!! $item->tuan !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}
							
							</td>
							 
							  <?php
								
								if ($item->lanhoc == 1) echo " <td>Học mới"; else echo " <td><b style='color: #FFF'>PHÒNG ĐÀO TẠO ĐÃ DUYỆT</b>";
							
								if (session()->get('emailadmin')){
								?>
                      
							<br/>
							 <a onclick="return confirm('Bạn có chắc chắn đổi lớp học phần này không? Đây là một thao tác rất nguy hiểm bạn cần cân nhắc trước khi thực hiện')" href="/admincp/chuyen-sinh-vien-lhp/<?php echo $item->svid;?>"><button type="button" class="btn btn-warning">Đổi lớp</button>  </a>
							 <a onclick="return confirm('Bạn có chắc chắn xóa SV ra khỏi lớp học phần này không? Đây là một thao tác rất nguy hiểm bạn cần cân nhắc trước khi thực hiện')" href="/admincp/xoa-lop-hoc-phan?id=<?php echo $item->svid;?>"><button type="button" class="btn btn-warning">Xóa LHP</button>  </a>
							 
							 
							<?php
							}
					  
					  ?>
					  </td>
					  </tr>
						  <?php $stt++;?>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                
				<h4> Tổng sô tín chỉ: <span style="color: red" id="sotc">0</span> TC</h4> 
            <h3> Số tiền học phí phải nộp <span style="color: red" id="tongtien">0 </span> VND</h3> 
			<hr/>
             

			
                    <div class="x_title">
                      <div class="col-md-12 col-sm-12 col-xs-12 daxacnhan">
							
                          <button type="button" <?php
						  if (session()->get('emailadmin') || session()->get('emailtv')){
							
						  }else{
							  echo "disabled";
						  }
						  ?> data-toggle="modal" data-target="#xacnhanlai" id="cfm" class="btn btn-danger btn-lg btn-block">Xác nhận khối lượng học tập</button>              
						  
						  <div>
			 
			<?php 
			echo $hoadon->ghichu;?>
			</div>
						  <!-- Modal -->
							<div class="modal fade" id="xacnhanlai" tabindex="-1" role="dialog" aria-hidden="true">
							  <div class="modal-dialog modal-dialog-centered" role="document">
								<div class="modal-content">
								  <div class="modal-header">
									<h5 class="modal-title" id="exampleModalLongTitle">Bạn chắc chắn với khối lượng học phần đăng ký</h5>

								  </div>
								  <div class="modal-body">
									<p>- Sinh viên kiểm tra các học phần đăng ký trong học kỳ này trước khi xác nhận. <code> Khoa sẽ không giải quyết những lỗi sau khi sinh viên đã xác nhận học</code></p>
									<!--<p>- Khoa sẽ bắt đầu thu học phí vào 1 ngày 07/01/2020 (đối với khóa 17, 18) và 11/02/2020 (đối với khóa 19), sinh viên cần chuẩn bị học phí để nộp tại Tổ Kế hoạch Tài chính (phòng A106) trong thời gian 01 ngày thông báo trên trên.</p>-->
									<!--<p> - Sau thời gian trên 16/8/2020 đối với khóa 17 và 23/8/2020 đối với khóa 19), sinh viên chưa xác nhận đăng ký khối lượng sẽ bị xóa khỏi lớp học phần</p>-->
									<p>- Sinh viên có nhu cầu khác về học ghép với các học phần đang mở sẵn hoặc đề nghị mở lớp riêng vui lòng thực hiện "Đăng ký học ghép" và "Khảo sát mở lớp mới". Tổ Đào tạo sẽ xem xét, cân đối và phản hồi cho sinh viên</p>
									
								  </div>
								  <div class="modal-footer">
									
									<button type="button" class="xacnhan btn btn-success">Đồng ý với khối lượng trên</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
								  </div>
								</div>
							  </div>
							</div>
						  
        <!-- /top tiles -->
<script type="text/javascript">
      
    function retriveNumberWithoutCommas(x) {
        return Number(x.trim().replace(/[.*+?^${}()|[\]\\,]/g, ""));
    }
    function formatNumber(num) {
        return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
    }
     var dic;
	 var table_svlhp_ids;
    $(document).ready(function() {
		
		
		function change(){
			table_svlhp_ids = "";
			// console.log(event);
            sotc = 0;
            tongtien = 0;
            dic = $(".flat:checked").map(function() {
                var tc = parseInt($('#stc' + $(this).val()).text());
				
				table_svlhp_ids += $(this).val()+"_";
				
				if (!isNaN(tc)){
					sotc += parseInt(tc);
				}
                tongtien += retriveNumberWithoutCommas($('#hp' + $(this).val()).text());
                return $(this).val();
            }).toArray();
			
			console.log(dic);
			table_svlhp_ids = table_svlhp_ids.replace("on_", "");
			
			  if (sotc >= 14) {
				  $("#cfm").prop('disabled', false);
			  }
			  <?php
			   if (session()->get('emailadmin') || session()->get('emailtv')){
			   }else{
			?>else {
				  $("#cfm").prop('disabled', true);
			  }
			  <?php
			   }
			   ?>
				  
            $("#sotc").text(sotc);
            $("#tongtien").text(formatNumber(tongtien));
            // alert(event.type + ' callback');
		}
		
		var $checkbox = $("#check-all");
			
		$checkbox.click();
		
		
        $('input').on('ifChanged', function(event) {
            change();
        }); 
		 
		let checkboxs = document.getElementsByTagName("input");
		  for(let i = 1; i < checkboxs.length ; i++) {
			checkboxs[i].checked = !checkboxs[i].checked;
		  }
		change();
	});
	
      function loadModelsButton(_masv)
      {
          var url = "{{ url('xac_nhan_hoc_ajax') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{masv:_masv, _token:token},function(data){
              $('.daxacnhan').html(data);
          });
      }

      $(document).ready(function(){
          $('.xacnhan').click(function(){
              window.location.href = "/<?php echo !isset($_GET['masv']) ? "sv" : "admincp";?>/xac-nhan-ok?arr="+table_svlhp_ids;
          });
      });
</script>
                        @else
							<?php
						if ($xacnhan != "HP"){
							?>
                          <button type="button" class="btn btn-danger" disabled="">Bạn chưa hoàn thành xác nhận khối lượng học tập</button>  
						<?php } else { ?>
                          <button type="button" class="btn btn-primary" disabled="">Bạn đã hoàn thành xác nhận khối lượng học tập</button>  
						<?php } ?>
					  
					  <?php
					  if (session()->get('emailtv') != "" || session()->get('emailctsv') != ""){
						  if ( session()->get('emailgv') != ""){}
						  else{
							?>
							
							 <a href="/admincp/xoa-xac-nhan?masv=<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>"><button type="button" class="btn btn-warning">Reset đăng ký khối lượng</button>  </a>
							 <a href="/admincp/sv-mien-hoc-phi?masv=<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>"><button type="button" class="btn btn-success">Xác nhận sinh viên miễn 100% học phí </button>  </a>
							<?php
							}
					  }
					  if (session()->get('emailadmin')){
						  ?>
					   <a href="/admincp/hoc-phi/kiemtratructrac?masv=<?php echo $ttSv->masv;?>&hocky=<?php echo $nhHienhanh->hocky;?>&namhoc=<?php echo $nhHienhanh->id;?>"><button class="btn btn-warning">Khắc phục trục trặc nộp HP chuyển lớp</button></a>
						<?php
					  }						
							  
					  
					  ?>
					  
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
			
			<h4> Tổng TC: <span style="color: red" id="sotc"><?php echo $tongtc;?></span> TC</h4> 
            
			<?php
			}else {//if ($xacnhan != "HP"){
			?>
			<div class="alert alert-danger"><strong>Cảnh báo</strong>
            <br/>Khối lượng đăng ký của bạn trong học kỳ này <span style="color: #FFF" id="sotc">gặp vấn đề</span>. Vui lòng <a style="color: yellow" href="https://fb.com/daotao.vku.udn.vn">inbox Fanpage Phòng Đào tạo</a> hoặc liên lạc 02363667113 để được hỗ trợ trước khi nộp học phí
			</div>
			
			
		
		
			<?php } ?>
			
			
			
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
			
			
			
                        @endif

			<!-- Price Information Section -->
			<div class="alert alert-info" style="margin-top: 20px;">
				<h4><i class="fa fa-info-circle"></i> Thông tin đơn giá học phí</h4>
				<p><strong>Lĩnh vực:</strong> <?php echo $hoadon->ten_linhvuc; ?></p>
				<table class="table table-bordered" style="background: white; margin-top: 10px;">
					<thead>
						<tr>
							<th>Loại học phần</th>
							<th>Đơn giá / Tín chỉ</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Học mới</td>
							<td><strong><?php echo number_format($hoadon->dongia_hocmoi); ?> VNĐ</strong></td>
						</tr>
						<tr>
							<td>Học lại / Học cải thiện</td>
							<td><strong><?php echo number_format($hoadon->dongia_hoclai); ?> VNĐ</strong></td>
						</tr>
					</tbody>
				</table>
				<?php if ($hoadon->ghichu != ""): ?>
				<p><em>Ghi chú: <?php echo $hoadon->ghichu; ?></em></p>
				<?php endif; ?>
			</div>

                       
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