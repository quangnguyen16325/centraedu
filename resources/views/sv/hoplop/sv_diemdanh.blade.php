<?php
$gv = DB::select("SELECT a.lopsh, b.tenlop, c.chucdanh, c.hodem, c.ten FROM table_lopsh_hoplop AS a, table_lopsh AS b, table_giangvien AS c WHERE a.lopsh = b.id AND c.id = b.gv_id AND a.id = ?", [$id]);
if ($gv == null) die();
?>
@extends(session()->get('emailgv') != "" ? 'gv.master' : 'sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
	<style>
	.div_avatar img {
		cursor:pointer;
	  transition: transform .5s ease;
	}
	.div_avatar:hover img {
	  transform: scale(3.5);
	}
	textarea {resize: auto; height: 70px; width:125px; padding:0px; }
	.btn {padding:0px; margin:0px}
	.table tr:hover {background: #e6ff1359 !important}
	input[list] {
		width: 100%;
	}
	</style>
	
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp sinh hoạt: <b><u>
		<?php
		
		echo $gv[0]->tenlop. "</u> - Chủ nhiệm ".$gv[0]->chucdanh." ".$gv[0]->hodem." ".$gv[0]->ten;
		?>
		</b></h2>
		<br class="clearfix"/>
		<br class="clearfix"/>
		
		<a href="<?php echo session()->get('emailgv') ? "/chunhiem/hoplop/bienban/" : "/sv/hoplop/";?><?php echo $id;?>/xem-bien-ban"><button class="btn btn-success">Ghi biên bản sinh hoạt</button></a>
		

    </div>

  </div>

		
		</div>
		
      <div class="x_content">

        <table  class=" table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th  class="hidden-xs"style="text-align:center">STT			
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-toggle-on" viewBox="0 0 16 16" style="padding-top: 4px;display: inline;">
				  <path d="M5 3a5 5 0 0 0 0 10h6a5 5 0 0 0 0-10H5zm6 9a4 4 0 1 1 0-8 4 4 0 0 1 0 8z"></path>
				</svg>
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" style="padding-top: 4px;display:none" class="bi bi-toggle-off" viewBox="0 0 16 16">
				  <path d="M11 4a4 4 0 0 1 0 8H8a4.992 4.992 0 0 0 2-4 4.992 4.992 0 0 0-2-4h3zm-6 8a4 4 0 1 1 0-8 4 4 0 0 1 0 8zM0 8a5 5 0 0 0 5 5h6a5 5 0 0 0 0-10H5a5 5 0 0 0-5 5z"></path>
				</svg>
			</th>
            <th class="hidden-xs">Mã SV</th>
            <th>Tên SV</th>
            <th>Lớp SH</th>
			<th>Điểm danh</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1;$comat=1; $email_vang = "";?>
		    
            @foreach($dssvlhp as $item)
		
              <tr class="even pointer">
                <td align="center" class="hidden-xs">
					<div class="div_stt">
					{!! $stt++ !!}
					</div>
					<div class="div_avatar" style="display:none">
						<img src="https://daotao.vku.udn.vn/uploads/sinhvien/<?php echo $item->masv;?>.jpg" height="30" />
					</div>
				</td>
				<?php
				if ($stt == 2){
					echo '<span style="display:none" id="daydu">'.$item->masv.'</span>';
				}
				?>
					<td class="hidden-xs ">
				  
                  <b style="font-size:15px" title="{!! $item->masv !!}">{!! $item->masv !!}</b> <br/>
				  
				  
                </td>
                <td class=" ">
				  
                  <b style="font-size:15px" title="{!! $item->masv !!}">{!! $item->hodem !!} {!! $item->ten !!}</b> <br/>
				  
				  
                </td>
			
				<td>
				LỚP <?php echo $gv[0]->tenlop;?><br/>
				</td>

                <td class=" " align="left">
                  <div class="x_content" style="margin:0px; padding:0px">
				  <?php
				  $nghi = DB::select("SELECT id FROM table_lopsh_diemdanh WHERE masv LIKE ? AND hoplop_id = ? AND DATE(ngaynghi) = ?", [$item->masv, $id, $currentDate]);
				 
				  ?>
                    @if(count($nghi)==0)
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px;display: none;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
                    @else
                      <a href="javascript:;" style="min-width: 100px;
    padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px; padding: 0px; font-size: 14px; display: none;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}"  data-id="{!! $item->masv !!}" >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
                    @endif
					
					
                  </div>
				  
                </td>
				
              </tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script type="text/javascript">
  
      $('.co-mat-btn').click(function () {
          // lấy id
		  $(this).hide();
		  $("#loading").show();
		  
		  
		  
			
			
			
          idHocSinh = $(this).data('id');
          var hoplop_id = "{!! $id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi + 1;
		  
              $.ajax({
                  type: "GET",
                  url: "{{ url('save_check_hoplop_vatmat') }}",
				  <?php
				  if (isset($_GET['currentDate'])){
				  ?>
				  data:{'masv':idHocSinh,'hoplop_id':hoplop_id, 'currentDate': '<?php echo $_GET['currentDate'];?>'},
				  <?php
				  }
				  else{
				  ?>
				  data:{'masv':idHocSinh,'hoplop_id':hoplop_id},
				  <?php
				  }
				  ?>
				  
                  success: function (data) {
					  
                      $('.' + idHocSinh + '-vang-btn').show();
                      $('.' + idHocSinh + '-co-mat-btn').hide();
                      if(solannghi >= 3)
                          $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                      else
                          $('.' + idHocSinh + '-solannghi').text(solannghi);
					  
					  $(this).show();
					  $("#loading").hide();
                  }
              });
			  
			  dem(-1);
			  
      });

	  function updateNote(id){
		 $("#loading").show();
		
		

			var url = "{{ url('save_note_gv') }}";
			var token = '{{ csrf_token() }}';
			var note = $.trim($("#note_"+id).val());

			$.post(url, {
				note: note,
				id: id,
				_token: token
			}, function (data) {
				
				 $("#loading").hide();
			});
		

	}
	
      $('.vang-btn').click(function () {
		  
		  $(this).hide();
		  $("#loading").show();
		  
		  email_vang = $("#allmail_vang").val();
		  
		  
		  
			
			
			
          idHocSinh = $(this).data('id');
		  
          var hoplop_id = "{!! $id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi - 1;

		  
			
          $.ajax({
              type: "GET",
              url: "{{ url('save_check_hoplop_comat') }}",
			  <?php
				  if (isset($_GET['currentDate'])){
				  ?>
				  data:{'masv':idHocSinh,'hoplop_id':hoplop_id, 'currentDate': '<?php echo $_GET['currentDate'];?>'},
				  <?php
				  }
				  else{
				  ?>
				  data:{'masv':idHocSinh,'hoplop_id':hoplop_id},
				  <?php
				  }
				  ?>
				  
              
              success: function (data) {
				  console.log(data);
                  $('.' + idHocSinh + '-vang-btn').hide();
                  $('.' + idHocSinh + '-co-mat-btn').show();
                  if(solannghi >= 3)
                      $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                  else
                      $('.' + idHocSinh + '-solannghi').text(solannghi);
				  $(this).hide();
				  $("#loading").hide();
              }
          });
		  dem(1);
      });
	  
	  function dem(count){
		  
		  $(".co-mat-btn").each(function( index ) {
			  if ($(this).css('display') == "inline-block"){
				  count++;
			  }
			});
			
			$("#total").html(count);
		
	  } 
	  function xoadiemdanh(id, ngay){
		  
		   $.get( "/gv/xoa-diem-danh/"+id+"?currentDate="+ngay, function( data ) {
				alert("Da vao"+data);

			});
	  }
	  
	  function didongdu(){
		  
		  idHocSinh = $("#daydu").html();
		  
		  var hoplop_id = "{!! $id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi + 1;

              $.ajax({
                  type: "GET",
                  url: "{{ url('save_check_vatmat') }}",
				   <?php
				  if (isset($_GET['currentDate'])){
				  ?>
				  data:{'masv':idHocSinh,'hoplop_id':hoplop_id, 'trangthai': 1, 'currentDate': '<?php echo $_GET['currentDate'];?>'},
				  <?php
				  }
				  else{
				  ?>
				  data:{'masv':idHocSinh,'hoplop_id':hoplop_id, 'trangthai': 1},
				  <?php
				  }
				  ?>
				  
                  success: function (data) {
                      alert("Đã cập nhật trạng thái lớp đầy đủ");
                  }
              });
		
	  }
	  $( document ).ready(function() {
		  
			
			dem(0);
			
			 $('.bi-toggle-off').click(function () {
				 $(".bi-toggle-off").hide();
				$(".bi-toggle-on").show();
				$(".div_stt").show();
				$(".div_avatar").hide();
			 });
			 $('.bi-toggle-on').click(function () {
				$(".bi-toggle-on").hide();
				$(".bi-toggle-off").show();
				$(".div_stt").hide();
				$(".div_avatar").show();
			 });
			
			
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 $(".ui-dialog").remove();
					 masv = $(this).attr("id");
					 $('#dialog'+masv).dialog();
					return false;
				 }
		});
		});
		
		
		
	 
  </script>
	<div style="text-align:center">
		Tổng sinh viên có mặt hôm nay <b><?php echo date('d/m/Y');?></b> là: <span onclick="dem()" id="total" style="font-size:18px"></span> sinh viên
		<br/>
		
		<?php
			if (isset($_GET['currentDate'])){
		?>
			<button onclick="xoadiemdanh('<?php echo $id;?>', '<?php echo $_GET['currentDate'];?>')" type="button" style="padding:10px" class="btn btn-success">Xóa điểm danh </button>
		<?php
			}
		?>
				
	</div>
	
	<img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <!-- /top tiles -->
<!-- /page content -->
@stop