

<style type="text/css">
    .ezl-carousel-indicators {
        top: 3%;        
    }
</style>

            </div>
        </div>
        <div style="height: 6px;"></div>
        <div class="table-responsive">
    
</div>

</div>

    <div style="height: 6px;"></div>
	
	
	<style>
	
	</style>
	
	
    <div class="shadow_footer" style=" padding:0px;" >
	
    <div class="container" style="padding:0px 0px !important;">
	<div style="display:none; padding:0px 8px" class="mobile_ver">
	<br/>
	<div style="font-weight:bold;color: #FFF; margin-bottom:10px">
	{{ setting('app.footer_text', 'Copyright © 2017-' . date("Y") . ' - Trường Đại học Công nghệ Thông tin & Truyền Thông Việt - Hàn, Đại học Đà Nẵng') }}								
	</div>
	
	<div style="color: #4a4949;" ><span class="glyphicon glyphicon-home"></span> Địa chỉ: {{ setting('app.address') }}<br/><span class="glyphicon glyphicon-phone-alt"></span> Điện thoại: 
	{{ setting('app.phone') }} 				 								
	
	&nbsp;<br/><span class="glyphicon glyphicon-envelope"></span> Email: {{ setting('app.support_email') }}
	</div>
	<br/>
	</div>
        <table>
            <tr style="vertical-align: top">
                <td style="width: 100%">
				
					
					
					<div id="footer" style="height:56px;">
						
						
						<div class="container clearfix">
							
							<div class="box2 footer_link" style="float:left; margin-top:10px;min-width:690px; text-align:left; color: #4a4949;">
								
								<div style="font-weight:bold;color: #FFF; margin-bottom:10px">
								{{ setting('app.footer_text', 'Copyright © 2017-' . date("Y")) }} - {{ lang(setting('app.school_name'), setting('app.school_name_en')) }}
								
								</div>
								<div style="color: #4a4949;" ><span class="glyphicon glyphicon-home"></span> {{ lang("Địa chỉ: " . setting('app.address'), "Address: " . setting('app.address_en')) }} <br/><span class="glyphicon glyphicon-phone-alt"></span> {{ lang("Điện thoại:", "Tel") }} 
								{{ setting('app.phone') }}						
								
								&nbsp;&nbsp;&nbsp;&nbsp;<span class="glyphicon glyphicon-envelope"></span> {{ setting('app.support_email') }}
								</div>
								
								
							</div>
							
						</div>
						
					</div>
					
                </td>
                
            </tr>
        </table>
    </div>
</div>
    

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/modernizr/2.6.2/modernizr.min.js"></script>
<script src="//code.jquery.com/jquery-2.2.1.min.js" crossorigin="anonymous"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.4/js/bootstrap.min.js"></script>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-118234607-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', '{{ setting("app.google_analytics_id") }}');
</script>

</body>
</html>
