@extends('sv.sv_master')
@section('content')

    <!-- page content -->
<?php

use App\Entity\Nganh;
$hoadon = Nganh::join('table_hocphi_dongia','table_hocphi_dongia.nganh_id','=','table_nganh.id')
            ->where('table_hocphi_dongia.namhoc',$nhHienhanh->id)
            ->where('table_hocphi_dongia.hocky',$nhHienhanh->hocky)
			->where('table_hocphi_dongia.nganh_id',$ttSv->nganh_id)
			->select('table_nganh.*','table_hocphi_dongia.*')
			->first();
			

?>
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
				@if($xacnhan == 0)
                  <div class="x_title">
                    <h2>Đăng ký tín chỉ</h2>
                    <div class="clearfix"></div>
                  </div>

                  <div class="x_content">

                   
					<code>Quản trị viên chú ý</code>
					<ul>
					<li>Số tín chỉ đăng kí tối thiểu: 14 tín chỉ.</li>
					<li>Số tín chỉ đăng kí tối đa: 26 tín chỉ.</li>
</ul>

<div class="row">
	<div class="col-md-6">
                    <div class="table-responsive">
                      <table class="table table-striped jambo_table bulk_action">
                        <thead>
                          <tr class="headings">
						      <th>STT</th>
                            <th>Tên lớp học phần</th>
                            <th align="center">Số TC</th>
                            <th>Giảng viên</th>
                            <th align="center">Thời khóa biểu</th>
								  <?php
								if (session()->get('emailadmin')){
							?>
							<?php
								}
								?>
                          </tr>
                        </thead>
                          <?php $stt = 1; ?>
                        <tbody>
                          @foreach($tkb as $item)
                          <tr>
						      <td align="center">{!! $stt !!}</td>
                              <td align="left">{!! $item->tenlop !!}
							  
							  </td>
							  <td id="stc{!!$item->svid!!}">{!!$item->sotc!!}</td>
                              <span style="display:none" id="hp{!!$item->svid!!}" value="78">{!! number_format($hoadon->dongia_hocmoi*$item->sotc) !!}</span>
                              <td align="left" width="30%">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                              <td align="left">{!! $item->tuan !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}</td>
							    </tr>
						  <?php $stt++;?>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                </div>
				
				<div class="col-md-6">
					 <div class="table-responsive">
                      <table class="table table-striped jambo_table bulk_action">
                        <thead>
                          <tr class="headings">
						      
                            <th>Tên lớp học phần</th>
                            <th align="center">Số TC</th>
                            <th>Giảng viên</th>
                            <th align="center">Thời khóa biểu</th>
								  <?php
								if (session()->get('emailadmin')){
							?>
							<?php
								}
								?>
                          </tr>
                        </thead>
                          <?php $stt = 1; ?>
                        <tbody>
						<?php
						$sql_nam = "SELECT * FROM table_namhoc_hocky WHERE hienhanh = 1";
							$results_nam = DB::select( $sql_nam );
							
							$namhoc = trim($results_nam[0]->id);
							$hocky = trim($results_nam[0]->hocky);
								
							
							$sql_loplythuyet = "SELECT a.* FROM table_lophocphan AS a, table_trongso_lhp AS b WHERE a.id = b.id_lhp AND b.id_trongso = 1 AND b.trongso = 0.1 AND a.lhp_id is null AND a.namhoc = ".$namhoc." AND a.hocky = ".$hocky." ORDER BY a.tenlop ";
							$results_lly = DB::select( $sql_loplythuyet );
						var_dump($results_lly);	
						die();
						?>	
						  @foreach($results_lly as $item)
                          <tr>
                              <td align="left">{!! $item->tenlop !!}
							  </td>
							  <td id="stc{!!$item->svid!!}">{!!$item->sotc!!}</td>
                              <span style="display:none" id="hp{!!$item->svid!!}" value="78">{!! number_format($hoadon->dongia_hocmoi*$item->sotc) !!}</span>
                              <td align="left" width="30%">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                              <td align="left">{!! $item->tuan !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}</td>
							    </tr>
						  <?php $stt++;?>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                
				</div>
			</div>
				<h4> Tổng sô tín chỉ: <span style="color: red" id="sotc">0</span> TC</h4> 
            <h3> Số tiền phải nộp <span style="color: red" id="tongtien">0 </span> VND</h3> 
             
            
			
                    <div class="x_title">
                      <div class="col-md-9 col-sm-9 col-xs-12 daxacnhan">
							
						  <!-- Modal -->
							<div class="modal fade" id="xacnhanlai" tabindex="-1" role="dialog" aria-hidden="true">
							  <div class="modal-dialog modal-dialog-centered" role="document">
								<div class="modal-content">
								  <div class="modal-header">
									<h5 class="modal-title" id="exampleModalLongTitle">Bạn chắc chắn với khối lượng học phần đăng ký</h5>

								  </div>
								  <div class="modal-body">
									<p>- Sinh viên kiểm tra các học phần đăng ký trong học kỳ này trước khi xác nhận. <code> Khoa sẽ không giải quyết những lỗi sau khi sinh viên đã xác nhận học</code></p>
									<p>- Khoa sẽ bắt đầu thu học phí từ <b>22/12/2019</b> đến <b>12/1/2020</b>, sinh viên cần chuẩn bị học phí để nộp tại Tổ Kế hoạch Tài chính (phòng A106) trong thời gian cho phép trên.</p>
									<p> - Sau thời gian trên, sinh viên chưa xác nhận đăng ký khối lượng và nộp học phí sẽ bị xóa khỏi lớp học phần</p>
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
			
			  if (sotc >= 14) $("#cfm").prop('disabled', false);
			  else $("#cfm").prop('disabled', true);
				  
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
                          <button type="button" class="btn btn-success" disabled="">Bạn đã hoàn thành xác nhận khối lượng học tập</button>  
					  
					  <?php
					   if (session()->get('emailtv') || session()->get('emailctsv') == ""){
						  if ( session()->get('emailgv') != ""){}
						  else{
							?>
							 <a href="/admincp/xoa-xac-nhan?masv=<?php echo $_GET['masv'];?>"><button type="button" class="btn btn-warning">Reset đăng ký khối lượng</button>  </a>
							 
							<?php
						  }
					  }
					  
					  ?>
					  
<br/>
<br/>

<?php

        
			
		 $hocphi  = \App\Entity\SVlophocphan::select('*')
				->join('table_hocphan','hocphan_id','table_hocphan.id')
				->join('table_lophocphan','idlop','table_lophocphan.id')
				->join('table_sinhvien','table_sinhvien.masv','table_svlophocphan.masv')
				->where('table_svlophocphan.masv',$ttSv->masv)
				->where('table_svlophocphan.namhoc',$nhHienhanh->id)
				->where('table_svlophocphan.hocky',$nhHienhanh->hocky)
				->where('table_svlophocphan.trangthai',1)
				->whereNull('table_lophocphan.lhp_id')
				->orderBy('table_lophocphan.tenlop')
				->get();
	
						

?>
<div class="x_title">
                    <h2>Nộp học phí tại Tổ Kế hoạch Tài Chính (V.A106) - Khu A</h2>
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
                        <th class="column-title">Tiền học</th>
                        <td>Hóa đơn</td>
                        <th class="bulk-actions" colspan="7">
                            <a class="antoo" style="color:#fff; font-weight:500;">Đã chọn ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                        </th>
                    </tr>
                </thead>
                <tbody>
				<?php
				$tien = 0;
				$tongtc= 0;
				?>
                  @if($hocphi == NULL || $hocphi=="")
                    <tr><td colspan="10">Chưa có hóa đơn</td></tr>
                  @else
                    @foreach ($hocphi as $key=>$hp)
				
				<?php
				if ($hp->trangthai == 2) continue;
				$tien += $hp->lanhoc==1 ? $hoadon->dongia_hocmoi*$hp->soTC  : $hoadon->dongia_hoclai*$hp->soTC;
				$tongtc +=$hp->soTC;
				?>
                    <tr class="even pointer">
                        
                       
					   <td class=" " align="center">{!! $key+1 !!}</td>
                        <td>{!!$hp->tenlop!!}</td>
                        
                        <td>{!!$hp->lanhoc!!}</td>
                        <td id="stc{!!$hp->hpid!!}">{{$hp->soTC}}</td>
						<td id="hp{!!$hp->hpid!!}" value="78">{!! number_format(($hp->lanhoc==1)?$hoadon->dongia_hocmoi*$hp->soTC:$hoadon->dongia_hoclai*$hp->soTC) !!}</td>
                         <td >{!! ($hp->dathu)?"Đã thu mã ".$hp->sobienlai:"" !!}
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
                            <a href="javascript: void(0)" onclick="inhoadon({{$str}})">In Hóa Đơn</a>
                            @endif
							
							  <?php if ($hp->lanhoc == 1) echo "Học mới"; else echo "<b style='color: red'>Học lại</b>";?>
                         </td>
                    </tr>
                    @endforeach
                  @endif
                </tbody>
            </table>
            
            <h3> Số tiền phải nộp <span style="color: red" id="tongtien">{!!number_format($tien)!!}</span> VND (Tổng: <span style="color: red" id="sotc">{!!$tongtc!!}</span> TC)</h3>
			
			<?php
			?>
			Danh sách hóa đơn:
    <table class="table table-bordered table-inverse table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <td>Số biên lai</td>
                <td>Số tiền</td>
                <td>Người thu</td>
                <td>Biên lai</td>
            </tr>
        </thead>
        <tbody>
            <tr>
      @if($hoadonlist == NULL || count($hoadonlist)==0)
            <tr><td colspan="5">
		<button type="submit" class="btn btn-danger" disabled="">Bạn chưa nộp học phí</button>  
		</td></tr>
            @else
        @foreach ($hoadonlist as $key=>$item)
          @if($item->sobienlai)
            <td> {{$key+1}} </td>
             <td> {{sprintf('%0' . 7 . 's', $item->sobienlai )}} </td>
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
                                 <td>{{number_format($tongtien)}}</td>
                                     <td>{{$item->hodem." ".$item->ten }}</td>
                                 <td>

                                <a href="javascript: void(0)" onclick="inhoadon({{$str}})">In Hóa Đơn Số {{$item->sobienlai}}</a>
                                </td>

                                 </tr>
        @endif
        @endforeach
      @endif
        </tbody>
    </table>
			
			
			
                        @endif
                       
                      </div>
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