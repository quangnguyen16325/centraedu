    
	 <div class="modal hide fade"  id="alert" style="dislay:block"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Thông báo</h4></div>
			  <div class="modal-body"><div class="alert alert-success">
					
						  Hệ thống cảnh báo:
							<hr/>
							
							<?php if ($array_doan != null){
								foreach ($array_doan as $da){
									echo $da."<hr/>";
								}
							}
							?>
							Trân trọng
							
			  </div>
			  </div></div></div></div>	 
		  <script type="text/javascript">
			$(window).on('load',function(){
				$('#alert').modal('show');
				$('#alert').attr('class', 'modal show fade in')
			});
			
			$( document ).ready(function() {
				$( ".close" ).click(function() {
					
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				  $( ".modal-open" ).removeClass("modal-open");
				});
				$( "#alert" ).click(function() {
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				  $( ".modal-open" ).removeClass("modal-open");
				});
			});
			
			
		</script>
		
