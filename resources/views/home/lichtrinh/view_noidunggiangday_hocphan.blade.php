@section('pageTitle', 'Cổng Thông tin đào tạo')
@include('home.common.header') 
<!-- page content -->
  <!-- top tiles --> <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
	 
	  <div class="alert alert-success">
		 Nội dung giảng dạy học phần <b><?php echo $lophp[0]->tenlop;?></b>
		</div>
	  
      </div>
    
	  
	  
	  <div class="row">
		<div class="col-md-12">
	  <div class="x_title" style="white-space: inherit !important">
	  
	  
		
		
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
		
		</div>
	  </div>
	  
    </div>
  </div>
@include('home.common.footer') 