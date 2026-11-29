<?php 
if (Session::get('messageType') != ""){ 
?>
	<script src="<?php echo BASE_URL ?>js/jquery.alerts.js" type="text/javascript"></script> 
	
			<script>
			
function checkSuccess(text, m, id)
{ 		
	jSuccess(text, m);
 	$("#"+id).focus();
 	return false;
}

function checkAlert(text, m, id)
{ 		
	jAlert(text, m);
 	$("#"+id).focus();
 	return false;
}
</script>
	
	<link href="<?php echo BASE_URL ?>css/jquery.alerts.css" rel="stylesheet" type="text/css" media="screen" />

	<script type="text/javascript">
		$(document).ready(function() {	
			<?php 
			if (Session::get('messageType') == "error"){					
			?>		
			checkAlert('<?php echo Session::get('message') ;?>', '<?php echo Session::get('messageTitle') ;?>');
			<?php
			}
			else
			{		 
			?>
			checkSuccess('<?php echo Session::get('message') ;?>', '<?php echo Session::get('messageTitle') ;?>');
			<?php
			}
			?>
		});
	</script>
	
<?php 
	Session::get('messageType', '');
	Session::get('message', '');
}
?>